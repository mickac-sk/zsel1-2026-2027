/* Program DETEKTYW LICZB. Program wczytuje liczbę od użytkownika i następnie wypisuje o niej raport:
* a) Czy liczba jest parzysta.
* b) Czy liczba jest pierwsza.
* c) Jak jest suma cyfr tej liczby.
* Każda z tych operacji ma być zapisana jako osobna funkcja.
*/
#include <iostream>
using namespace std;

bool CzyParzysta(int liczbaDoSprawdzenia) {
    int reszta = liczbaDoSprawdzenia % 2;
    if (reszta == 0) {
        return true;
    }
    else {
        return false;
    }
}

int main()
{
    int liczba;
    cout << "Podaj liczbe do analizy: ";
    cin >> liczba;

    // Dane liczby: 2
    cout << "Dane liczby: " << liczba << endl;
    // Parzysta: tak
    if (CzyParzysta(liczba)) {
        // kiedy prawda
        cout << "Parzysta: tak" << endl;
    }
    else {
        // kidy fałsz
        cout << "Parzysta: nie" << endl;
    }
    // Pierwsza: tak
    // Suma cyfr: 2

    return 0;
}