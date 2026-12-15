#include <iostream>
using namespace std;

void dodajVal(int x){
    x = x + 10;
}
void dodajRef(int& x){ 
    x = x + 10; 
}

void PrzedstawAdama() {
    string imie = "Adam";
    cout << "Witaj, " << imie << endl;
}

int main()
{
    int a = 7;

    cout << "a = " << a << " | &a = " << &a << endl;
    return 0;
}



