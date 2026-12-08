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
    return 0;
}